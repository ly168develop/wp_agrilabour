(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.employer = factory());
}(this, function () {
    'use strict';
    let varGlobal = {
        jobId: 0
    }
    let employer = {
        // initJobId: function(job_id){
        //     varGlobal.jobId = Number(job_id);
        // },
        deleteJob: function (job_id, nonce) {
            swal.confirmDelete({
                action: "delete_job",
                id: job_id,
                nonce: nonce,
                url: adminPostUrl
            });
        }
    }

    var self = employer;

    jQuery(document).ready(function ($) {
        $(".btn_delete_job").on('click', function (e) {
            e.preventDefault();
            const job_id = Number($(this).data('id'));
            const nonce = $(this).data('nonce');
            self.deleteJob(job_id, nonce);
        });
    });

    return self;
}));
