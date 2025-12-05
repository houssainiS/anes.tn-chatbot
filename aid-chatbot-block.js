const { registerBlockType } = wp.blocks;
const { createElement: el } = wp.element;

registerBlockType('aid/chatbot', {
    title: 'Aid Chatbot',
    icon: 'format-chat',
    category: 'widgets',
    supports: { inserter: false }, // hides it from the block inserter
    edit: () => el('p', {}, 'Aid Chatbot is automatically added sitewide.'),
    save: () => null // Server-rendered via PHP
});
