// Small UI enhancement: remove skeleton class after a short load animation
(function(){
    function removeSkeleton(){
        document.documentElement.classList.remove('skeleton-active');
        document.documentElement.classList.add('skeleton-loaded');
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function(){ setTimeout(removeSkeleton, 700); });
    } else {
        setTimeout(removeSkeleton, 700);
    }
})();
