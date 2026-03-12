(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.mp3 = factory());
}(this, function () {
    'use strict';

    let varGlobal = {
        audioFile: null,
        musicIndex: 0,
        musicList: [],
        lastSaved: 0
    };

    let mp3 = {

        init: function (list) {

            if (!Array.isArray(list) || !list.length) {
                console.warn('MP3 playlist empty');
                return;
            }

            varGlobal.musicList = list;

            jQuery(function ($) {

                self.initMP3File();
                self.trackingActivationTab();

                // unlock autoplay
                $(document).one('click mousedown touchstart', function () {

                    let savedTime = localStorage.getItem('musicTime');

                    if (savedTime) {
                        varGlobal.audioFile.currentTime = parseFloat(savedTime) || 0;
                    }

                    self.play();

                });

            });

        },

        initMP3File: function () {

            let $audio = $('#bgMusic');
            if (!$audio.length) return;

            varGlobal.audioFile = $audio[0];

            varGlobal.audioFile.volume = 0.3

            varGlobal.musicIndex = parseInt(localStorage.getItem('musicIndex')) || 0;

            if (varGlobal.musicIndex >= varGlobal.musicList.length) {
                varGlobal.musicIndex = 0;
            }

            self.loadMusic(varGlobal.musicIndex);

            $audio.on('timeupdate', function () {

                const time = Math.floor(varGlobal.audioFile.currentTime);

                if (time !== varGlobal.lastSaved && time % 3 === 0) {

                    localStorage.setItem('musicTime', time);
                    localStorage.setItem('musicIndex', varGlobal.musicIndex);

                    varGlobal.lastSaved = time;
                }

            });

            $audio.on('ended', function () {
                self.next();
            });

        },

        loadMusic: function (index) {

            if (!varGlobal.musicList[index]) return;

            varGlobal.musicIndex = index;
            varGlobal.lastSaved = 0;

            varGlobal.audioFile.src = varGlobal.musicList[index];
            varGlobal.audioFile.load();

        },

        next: function () {

            varGlobal.musicIndex++;

            if (varGlobal.musicIndex >= varGlobal.musicList.length) {
                varGlobal.musicIndex = 0;
            }

            localStorage.setItem('musicIndex', varGlobal.musicIndex);
            localStorage.setItem('musicTime', 0);

            self.loadMusic(varGlobal.musicIndex);
            self.play();

        },

        play: function () {

            if (!varGlobal.audioFile) return;

            varGlobal.audioFile.play().catch(function (err) {
                console.log('Autoplay blocked:', err);
            });

        },

        pause: function () {

            if (!varGlobal.audioFile) return;

            varGlobal.audioFile.pause();

        },

        toggle: function () {

            if (!varGlobal.audioFile) return;

            var $icon = $('#toggle__music')
                .toggleClass("music-playing")
                .find('svg');

            $icon.toggleClass("fa-volume-high fa-volume-xmark");

            if (varGlobal.audioFile.paused) {
                self.play();
            } else {
                self.pause();
            }

        },

        trackingActivationTab: function () {

            let wasPlaying = false;

            document.addEventListener("visibilitychange", function () {

                if (!varGlobal.audioFile) return;

                if (document.hidden) {

                    wasPlaying = !varGlobal.audioFile.paused;
                    self.pause();

                } else {

                    if (wasPlaying) {
                        self.play();
                    }

                }

            });

        },

    };

    var self = mp3;

    jQuery(document).ready(function ($) {
        $("#toggle__music").on('click', function () {
            self.toggle();
        });
    })

    return self;

}));