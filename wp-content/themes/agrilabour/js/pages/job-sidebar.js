(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.jobsidebar = factory());
}(this, function () {
    'use strict';
    let varGlobal = {
        recruitmentPage: '',
    }
    let jobsidebar = {
        recruitmentInitURL: function (url) {
            varGlobal.recruitmentPage = url;
        },
        filterRecruitments: function () {
            const params = [];

            // Job Category
            const jobCategoryIds = $('input[name="job_category[]"]:checked')
                .map(function () {
                    return this.value;
                })
                .get();

            if (jobCategoryIds.length) {
                params.push(`catids=${jobCategoryIds.join(',')}`);
            }

            // Job Type
            const jobTypeIds = $('input[name="job_type[]"]:checked')
                .map(function () {
                    return this.value;
                })
                .get();

            if (jobTypeIds.length) {
                params.push(`typeids=${jobTypeIds.join(',')}`);
            }

            // Job Location
            const jobLocationIds = $('input[name="job_location[]"]:checked')
                .map(function () {
                    return this.value;
                })
                .get();

            if (jobLocationIds.length) {
                params.push(`locids=${jobLocationIds.join(',')}`);
            }

            const keyword = $("input[name='search']").val().trim();

            if (keyword.length) {
                const slugKeyword = keyword
                    .toLowerCase()
                    .replace(/\s+/g, '-')
                    .replace(/[^\w\-]+/g, '');

                params.push(`search=${slugKeyword}`);
            }

            // Redirect
            const queryString = params.join('&');
            // const currentURL = window.location.pathname;
            const currentURL = varGlobal.recruitmentPage;

            window.location.href = queryString
                ? `${currentURL}?${queryString}`
                : currentURL;
        }
    }

    var self = jobsidebar;

    jQuery(document).ready(function ($) {
        $('.btn-filter-job').on('click', function () {
            self.filterRecruitments();
        });

    });

    return self;
}));
