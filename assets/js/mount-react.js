
// Mount Components
document.addEventListener('DOMContentLoaded', () => {
    const islands = document.querySelectorAll('[data-sh-island]');
    islands.forEach(island => {
        const componentName = island.dataset.shIsland;
        const Component = SH_COMPONENTS[componentName];

        if (Component) {
            // Get all data attributes as props
            const props = Object.assign({}, island.dataset);

            // Render
            const root = ReactDOM.createRoot(island);
            root.render(React.createElement(Component, props));
        }
    });
});
