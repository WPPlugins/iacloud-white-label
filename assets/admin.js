/* White Label by iacloud — settings screen */
( function ( $ ) {
	'use strict';

	var $root = $( '.iacwl' );
	if ( ! $root.length ) {
		return;
	}

	// Tabs (remembered in the URL hash, so saving returns to the same tab).
	function openTab( slug ) {
		var $tab = $root.find( '.iacwl-tab[data-tab="' + slug + '"]' );
		if ( ! $tab.length ) {
			$tab = $root.find( '.iacwl-tab' ).first();
			slug = $tab.data( 'tab' );
		}
		$root.find( '.iacwl-tab' ).removeClass( 'is-active' ).attr( 'aria-selected', 'false' );
		$tab.addClass( 'is-active' ).attr( 'aria-selected', 'true' );
		$root.find( '.iacwl-panel' ).removeClass( 'is-active' );
		$root.find( '.iacwl-panel[data-panel="' + slug + '"]' ).addClass( 'is-active' );
		var $panel = $root.find( '.iacwl-panel[data-panel="' + slug + '"]' );
		$root.find( '.iacwl-save' ).toggle( slug !== 'pro' && ! $panel.is( '[data-nosave]' ) );
		$root.find( '.iacwl-tools' ).toggle( slug === 'advanced' );
		var $ref = $root.find( 'input[name="_wp_http_referer"]' );
		if ( $ref.length ) {
			$ref.val( $ref.val().split( '#' )[ 0 ] + '#' + slug );
		}
	}
	$root.on( 'click', '.iacwl-tab', function ( e ) {
		e.preventDefault();
		var slug = $( this ).data( 'tab' );
		history.replaceState( null, '', '#' + slug );
		openTab( slug );
	} );
	openTab( ( window.location.hash || '' ).replace( '#', '' ) );
	$( window ).on( 'hashchange', function () {
		openTab( ( window.location.hash || '' ).replace( '#', '' ) );
	} );

	// Login preview.
	function val( key ) {
		return $root.find( '[data-key="' + key + '"]' ).val() || '';
	}
	function preview() {
		var $p = $root.find( '[data-preview="login"]' );
		if ( ! $p.length ) {
			return;
		}
		$p.css( 'background-color', val( 'login_bg_color' ) || '#f0f2f5' );
		$p.css( 'background-image', val( 'login_bg_image' ) ? 'url("' + val( 'login_bg_image' ) + '")' : 'none' );
		if ( val( 'login_logo' ) ) {
			$p.find( '.iacwl-lp-logo' ).css( 'background-image', 'url("' + val( 'login_logo' ) + '")' );
		}
		$p.find( '.iacwl-lp-logo' ).css( 'height', Math.round( ( parseInt( val( 'login_logo_height' ), 10 ) || 84 ) * 0.7 ) + 'px' );
		$p.find( '.iacwl-lp-form b' ).css( 'background', val( 'accent' ) || '#2271b1' );
	}

	// Color pickers.
	$root.find( '.iacwl-color' ).wpColorPicker( {
		change: function () {
			setTimeout( preview, 0 );
		},
		clear: function () {
			setTimeout( preview, 0 );
		}
	} );
	$root.on( 'input change', '[data-key]', preview );

	// Image picker (media library).
	$root.on( 'click', '.iacwl-media-pick', function ( e ) {
		e.preventDefault();
		var $box = $( this ).closest( '.iacwl-media-box' );
		var frame = wp.media( {
			title: window.iacwlAdmin.choose,
			button: { text: window.iacwlAdmin.use },
			library: { type: 'image' },
			multiple: false
		} );
		frame.on( 'select', function () {
			var url = frame.state().get( 'selection' ).first().toJSON().url;
			$box.find( 'input' ).val( url ).trigger( 'change' );
			$box.find( 'img' ).attr( 'src', url ).prop( 'hidden', false );
			$box.find( '.iacwl-media-clear' ).prop( 'hidden', false );
		} );
		frame.open();
	} );
	$root.on( 'click', '.iacwl-media-clear', function ( e ) {
		e.preventDefault();
		var $box = $( this ).closest( '.iacwl-media-box' );
		$box.find( 'input' ).val( '' ).trigger( 'change' );
		$box.find( 'img' ).attr( 'src', '' ).prop( 'hidden', true );
		$( this ).prop( 'hidden', true );
	} );

	// Ticking a top menu ticks its submenus.
	$root.on( 'change', '.iacwl-tree-top input', function () {
		$( this ).closest( '.iacwl-tree-item' ).find( 'ul input:not(:disabled)' ).prop( 'checked', this.checked );
	} );

	// Role switcher (Pro).
	$root.on( 'click', '.iacwl-role-btn', function ( e ) {
		e.preventDefault();
		var role = $( this ).data( 'role' );
		$root.find( '.iacwl-role-btn' ).removeClass( 'is-active' );
		$( this ).addClass( 'is-active' );
		$root.find( '.iacwl-role-panel' ).removeClass( 'is-active' );
		$root.find( '.iacwl-role-panel[data-role="' + role + '"]' ).addClass( 'is-active' );
	} );

	// Admin preview (Pro): mock of the whole admin with the current values.
	function isDark( hex ) {
		hex = ( hex || '' ).replace( '#', '' );
		if ( hex.length === 3 ) {
			hex = hex.replace( /(.)/g, '$1$1' );
		}
		if ( hex.length !== 6 ) {
			return true;
		}
		var r = parseInt( hex.substr( 0, 2 ), 16 ), g = parseInt( hex.substr( 2, 2 ), 16 ), b = parseInt( hex.substr( 4, 2 ), 16 );
		return ( 0.299 * r + 0.587 * g + 0.114 * b ) < 150;
	}
	function adminPreview() {
		var $m = $root.find( '[data-preview="admin"]' );
		if ( ! $m.length ) {
			return;
		}
		var menu = val( 'menu_bg' ) || '#1d2327';
		var accent = val( 'accent' ) || '#2271b1';
		var modern = $root.find( 'input[name$="[modern_ui]"]' ).is( ':checked' );
		var radius = modern ? ( parseInt( val( 'ui_radius' ), 10 ) || 0 ) : 0;
		var ink = isDark( menu ) ? 'rgba(255,255,255,.55)' : 'rgba(0,0,0,.35)';
		$m.css( { '--m-bg': menu, '--m-ink': ink, '--m-accent': accent, '--m-on': isDark( accent ) ? '#fff' : '#1d2327', '--m-r': radius + 'px' } );
		$m.toggleClass( 'is-modern', modern );
		var logo = val( 'menu_logo' );
		$m.find( '.iacwl-mock-logo' ).css( { 'background-image': logo ? 'url("' + logo + '")' : 'none', height: logo ? Math.round( ( parseInt( val( 'menu_logo_height' ), 10 ) || 40 ) * 0.5 ) + 'px' : 0 } );
		var icon = val( 'toolbar_icon' );
		$m.find( '.iacwl-mock-bar i' ).css( 'background-image', icon ? 'url("' + icon + '")' : '' ).toggleClass( 'has-img', !! icon );
	}
	$root.on( 'input change', '[data-key], input[name$="[modern_ui]"]', adminPreview );
	$root.find( '.iacwl-color' ).each( function () {
		$( this ).on( 'irischange', function () {
			setTimeout( adminPreview, 0 );
		} );
	} );
	setInterval( function () {
		// Color pickers do not always fire events: keep the preview in sync.
		if ( $root.find( '[data-preview="admin"]:visible' ).length ) {
			adminPreview();
		}
	}, 400 );

	// Icon picker (Pro).
	var icons = ( window.iacwlAdmin && window.iacwlAdmin.icons ) || [];
	function iconHtml( v ) {
		if ( ! v ) {
			return '';
		}
		if ( v.indexOf( 'dashicons-' ) === 0 ) {
			return '<span class="dashicons ' + v.replace( /[^a-z0-9-]/g, '' ) + '"></span>';
		}
		return $( '<img alt="">' ).attr( 'src', v )[ 0 ].outerHTML;
	}
	function drawIcon( $btn ) {
		var v = $btn.siblings( 'input' ).val();
		$btn.html( iconHtml( v || $btn.data( 'default' ) ) ).toggleClass( 'is-custom', !! v );
	}
	$root.find( '.iacwl-icon-pick' ).each( function () {
		drawIcon( $( this ) );
	} );
	var $pop = $( '<div class="iacwl-icon-pop" hidden></div>' ).appendTo( 'body' );
	var html = '<div class="iacwl-icon-grid">';
	icons.forEach( function ( name ) {
		html += '<button type="button" data-icon="dashicons-' + name + '" title="' + name + '"><span class="dashicons dashicons-' + name + '"></span></button>';
	} );
	html += '</div><p><button type="button" class="button iacwl-icon-img">' + window.iacwlAdmin.image + '</button> <button type="button" class="button-link iacwl-icon-reset">' + window.iacwlAdmin.original + '</button></p>';
	$pop.html( html );
	var $current = null;
	$root.on( 'click', '.iacwl-icon-pick', function ( e ) {
		e.preventDefault();
		e.stopPropagation();
		$current = $( this );
		var o = $current.offset();
		$pop.prop( 'hidden', false ); $pop.css( { top: o.top + $current.outerHeight() + 6, left: Math.max( 10, Math.min( o.left - 260, $( document.body ).width() - $pop.outerWidth() - 16 ) ) } );
	} );
	function setIcon( v ) {
		if ( ! $current ) {
			return;
		}
		$current.siblings( 'input' ).val( v );
		drawIcon( $current );
		$pop.prop( 'hidden', true );
	}
	$pop.on( 'click', '[data-icon]', function () {
		setIcon( $( this ).data( 'icon' ) );
	} );
	$pop.on( 'click', '.iacwl-icon-reset', function () {
		setIcon( '' );
	} );
	$pop.on( 'click', '.iacwl-icon-img', function () {
		var frame = wp.media( { title: window.iacwlAdmin.choose, button: { text: window.iacwlAdmin.use }, library: { type: 'image' }, multiple: false } );
		var $target = $current;
		$pop.prop( 'hidden', true );
		frame.on( 'select', function () {
			$current = $target;
			setIcon( frame.state().get( 'selection' ).first().toJSON().url );
		} );
		frame.open();
	} );
	$pop.on( 'click', function ( e ) {
		e.stopPropagation();
	} );
	$( document ).on( 'click keydown', function ( e ) {
		if ( e.type === 'click' || e.key === 'Escape' ) {
			$pop.prop( 'hidden', true );
		}
	} );

	// Deleting a role cannot be undone: ask first.
	$root.on( 'submit', '.iacwl-danger', function ( e ) {
		if ( ! window.confirm( window.iacwlAdmin.confirmDelete ) ) {
			e.preventDefault();
		}
	} );

	preview();
	adminPreview();
}( jQuery ) );
