/**
 * Hàng Thái Chính Hãng - tương tác giao diện.
 * Không phụ thuộc thư viện ngoài.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		setupCategoryDropdown();
		setupProductTabs();
		setupSortAutoSubmit();
	} );

	/** Nút "Danh mục sản phẩm" mở / đóng danh sách (dùng chính trên mobile). */
	function setupCategoryDropdown() {
		var toggle = document.getElementById( 'th-cat-toggle' );
		var panel = document.getElementById( 'th-cat-dropdown' );

		if ( ! toggle || ! panel ) {
			return;
		}

		toggle.addEventListener( 'click', function ( event ) {
			event.stopPropagation();
			var isOpen = ! panel.hidden;
			panel.hidden = isOpen;
			toggle.setAttribute( 'aria-expanded', String( ! isOpen ) );
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( panel.hidden ) {
				return;
			}
			if ( ! panel.contains( event.target ) && ! toggle.contains( event.target ) ) {
				panel.hidden = true;
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && ! panel.hidden ) {
				panel.hidden = true;
				toggle.setAttribute( 'aria-expanded', 'false' );
				toggle.focus();
			}
		} );
	}

	/** Tab ở trang chi tiết sản phẩm. */
	function setupProductTabs() {
		var blocks = document.querySelectorAll( '[data-th-tabs]' );

		Array.prototype.forEach.call( blocks, function ( block ) {
			var buttons = block.querySelectorAll( '[data-th-tab]' );
			var panels = block.querySelectorAll( '[data-th-panel]' );

			Array.prototype.forEach.call( buttons, function ( button ) {
				button.addEventListener( 'click', function () {
					var target = button.getAttribute( 'data-th-tab' );

					Array.prototype.forEach.call( buttons, function ( other ) {
						var active = other === button;
						other.classList.toggle( 'active', active );
						other.setAttribute( 'aria-selected', String( active ) );
					} );

					Array.prototype.forEach.call( panels, function ( panel ) {
						panel.hidden = panel.getAttribute( 'data-th-panel' ) !== target;
					} );
				} );
			} );
		} );
	}

	/** Đổi cách sắp xếp là tải lại danh sách ngay. */
	function setupSortAutoSubmit() {
		var select = document.getElementById( 'th-orderby' );

		if ( ! select || ! select.form ) {
			return;
		}

		select.addEventListener( 'change', function () {
			select.form.submit();
		} );
	}
} )();
