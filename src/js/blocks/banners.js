const slider = require('../modules/slider.js');

/* Block banners */
const banners = document.querySelector('.main__banners');

if(banners){
    slider.createSlider(banners, {
        'autoplay': false,
        'autoplayTime': 3000
    });
}