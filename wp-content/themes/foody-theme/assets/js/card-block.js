( function () {
	'use strict';

	if ( ! window.wc || ! window.wc.wcBlocksRegistry || ! window.wp || ! window.wp.element ) {
		return;
	}

	var registerPaymentMethod = window.wc.wcBlocksRegistry.registerPaymentMethod;
	var getSetting            = window.wc.wcSettings.getSetting;
	var el                    = window.wp.element.createElement;
	var useState              = window.wp.element.useState;
	var useEffect             = window.wp.element.useEffect;
	var decodeEntities        = ( window.wp.htmlEntities && window.wp.htmlEntities.decodeEntities ) || function ( s ) { return s; };

	var settings = getSetting( 'foody_card_data', {} );
	var label    = decodeEntities( settings.title || 'Credit / Debit Card' );

	function formatCardNumber( val ) {
		return val.replace( /\D/g, '' ).slice( 0, 19 ).replace( /(.{4})/g, '$1 ' ).trim();
	}

	function formatExpiry( val ) {
		var digits = val.replace( /\D/g, '' ).slice( 0, 4 );
		if ( digits.length >= 3 ) {
			return digits.slice( 0, 2 ) + '/' + digits.slice( 2 );
		}
		return digits;
	}

	function CardContent( props ) {
		var eventRegistration = props.eventRegistration;
		var emitResponse      = props.emitResponse;
		var onPaymentSetup    = eventRegistration.onPaymentSetup;

		var _h = useState( '' ), holder = _h[0], setHolder = _h[1];
		var _n = useState( '' ), number = _n[0], setNumber = _n[1];
		var _e = useState( '' ), expiry = _e[0], setExpiry = _e[1];
		var _c = useState( '' ), cvv    = _c[0], setCvv    = _c[1];

		useEffect( function () {
			var unsubscribe = onPaymentSetup( function () {
				var rawNum = number.replace( /\D/g, '' );
				if ( ! holder.trim() ) {
					return { type: emitResponse.responseTypes.ERROR, message: 'Please enter the cardholder name.' };
				}
				if ( rawNum.length < 13 || rawNum.length > 19 ) {
					return { type: emitResponse.responseTypes.ERROR, message: 'Please enter a valid card number.' };
				}
				if ( ! /^(0[1-9]|1[0-2])\/\d{2}$/.test( expiry.trim() ) ) {
					return { type: emitResponse.responseTypes.ERROR, message: 'Please enter expiry in MM/YY format.' };
				}
				if ( cvv.replace( /\D/g, '' ).length < 3 ) {
					return { type: emitResponse.responseTypes.ERROR, message: 'Please enter a valid 3 or 4 digit CVV.' };
				}
				return {
					type: emitResponse.responseTypes.SUCCESS,
					meta: {
						paymentMethodData: {
							foody_card_holder: holder.trim(),
							foody_card_number: rawNum,
							foody_card_expiry: expiry.trim(),
							foody_card_cvv: cvv.replace( /\D/g, '' )
						}
					}
				};
			} );
			return unsubscribe;
		}, [ onPaymentSetup, holder, number, expiry, cvv ] );

		return el(
			'div',
			{ className: 'foody-card-block-fields' },
			settings.description ? el( 'p', { style: { marginBottom: '12px' } }, decodeEntities( settings.description ) ) : null,
			settings.testmode ? el( 'p', { style: { fontSize: '12px', color: '#666', marginBottom: '12px' } }, 'Sandbox Test Mode is active.' ) : null,
			el(
				'div',
				{ style: { display: 'grid', gap: '12px' } },
				el(
					'div',
					null,
					el( 'label', { htmlFor: 'foody-blk-holder', style: { display: 'block', marginBottom: '4px', fontWeight: 500 } }, 'Cardholder Name *' ),
					el( 'input', {
						id: 'foody-blk-holder',
						type: 'text',
						value: holder,
						placeholder: 'John Doe',
						autoComplete: 'cc-name',
						style: { width: '100%', padding: '10px 12px', border: '1px solid #ced4da' },
						onChange: function ( ev ) { setHolder( ev.target.value ); }
					} )
				),
				el(
					'div',
					null,
					el( 'label', { htmlFor: 'foody-blk-number', style: { display: 'block', marginBottom: '4px', fontWeight: 500 } }, 'Card Number *' ),
					el( 'input', {
						id: 'foody-blk-number',
						type: 'text',
						inputMode: 'numeric',
						value: number,
						placeholder: '4111 1111 1111 1111',
						autoComplete: 'cc-number',
						style: { width: '100%', padding: '10px 12px', border: '1px solid #ced4da' },
						onChange: function ( ev ) { setNumber( formatCardNumber( ev.target.value ) ); }
					} )
				),
				el(
					'div',
					{ style: { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '12px' } },
					el(
						'div',
						null,
						el( 'label', { htmlFor: 'foody-blk-expiry', style: { display: 'block', marginBottom: '4px', fontWeight: 500 } }, 'Expiry (MM/YY) *' ),
						el( 'input', {
							id: 'foody-blk-expiry',
							type: 'text',
							inputMode: 'numeric',
							value: expiry,
							placeholder: 'MM/YY',
							autoComplete: 'cc-exp',
							style: { width: '100%', padding: '10px 12px', border: '1px solid #ced4da' },
							onChange: function ( ev ) { setExpiry( formatExpiry( ev.target.value ) ); }
						} )
					),
					el(
						'div',
						null,
						el( 'label', { htmlFor: 'foody-blk-cvv', style: { display: 'block', marginBottom: '4px', fontWeight: 500 } }, 'CVV / CVC *' ),
						el( 'input', {
							id: 'foody-blk-cvv',
							type: 'password',
							inputMode: 'numeric',
							maxLength: 4,
							value: cvv,
							placeholder: '123',
							autoComplete: 'cc-csc',
							style: { width: '100%', padding: '10px 12px', border: '1px solid #ced4da' },
							onChange: function ( ev ) { setCvv( ev.target.value.replace( /\D/g, '' ).slice( 0, 4 ) ); }
						} )
					)
				)
			)
		);
	}

	function CardLabel( props ) {
		var PaymentMethodLabel = props.components.PaymentMethodLabel;
		return el( PaymentMethodLabel, { text: label } );
	}

	registerPaymentMethod( {
		name: 'foody_card',
		label: el( CardLabel, null ),
		content: el( CardContent, null ),
		edit: el( CardContent, null ),
		canMakePayment: function () { return true; },
		ariaLabel: label,
		supports: {
			features: settings.supports || [ 'products' ]
		}
	} );
} )();
