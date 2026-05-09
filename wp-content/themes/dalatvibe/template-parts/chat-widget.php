<?php
/**
 * Chat Widget Template Part
 *
 * @package DalatVibe
 */
?>
<div class="dv-chat-widget" id="dv-chat-widget">
	<!-- Chat Window -->
	<div class="dv-chat-window" id="dv-chat-window" role="dialog" aria-label="Chat with Dalat Guide" style="display:none;">
		<div class="dv-chat-header">
			<div class="dv-chat-header-left">
				<i data-lucide="sparkles" class="dv-icon-sm"></i>
				<h3 class="font-tenor" data-i18n="chat.title">Dalat AI Guide</h3>
			</div>
			<button class="dv-chat-close" id="dv-chat-close" aria-label="Close chat">
				<i data-lucide="x" class="dv-icon-sm"></i>
			</button>
		</div>
		<div class="dv-chat-messages" id="dv-chat-messages"></div>
		<div class="dv-chat-input-area">
			<input type="text" id="dv-chat-input" class="dv-chat-input" placeholder="Ask about Dalat..." data-i18n-placeholder="chat.placeholder" />
			<button class="dv-chat-send" id="dv-chat-send" aria-label="Send message" disabled>
				<i data-lucide="send" class="dv-icon-sm"></i>
			</button>
		</div>
	</div>

	<!-- FAB Button -->
	<button class="dv-chat-fab" id="dv-chat-fab" aria-label="Open chat assistant">
		<i data-lucide="sparkles" class="dv-icon-md"></i>
	</button>
</div>
