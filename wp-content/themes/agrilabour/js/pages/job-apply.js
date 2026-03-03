(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.apply = factory());
}(this, function () {
    'use strict';

    let varGlobal = {
        totalSteps: $('.form-step').length,
        currentStep: 1,
        employerId: 0,
        candidateId: 0,
        jobId: 0,
    }

    let apply = {
        init: function (employerId, candidateId, jobId) {
            varGlobal.employerId = Number(employerId);
            varGlobal.candidateId = Number(candidateId);
            varGlobal.jobId = Number(jobId);

            // self.loadingForm();
            self.updateApplyJobUI();

            $('.form-loading').fadeOut(200);
            $('#applyJobForm').removeClass('form-hidden');
        },
        loadingForm: function () {
            const savedData = localStorage.getItem('apply_form');
            const savedStep = localStorage.getItem('apply_step');
            if (savedData) {
                const savedDataParse = JSON.parse(savedData);
                if (savedDataParse && savedDataParse.data) {
                    savedDataParse.data.forEach(function (item) {
                        $('[name="' + item.name + '"]').val(item.value);
                    });
                }
            }

            if (savedStep) {
                varGlobal.currentStep = parseInt(savedStep);
            }
        },
        updateApplyJobUI: function () {
            $('.form-step').removeClass('active');
            $('.form-step[data-step="' + varGlobal.currentStep + '"]').addClass('active');

            // Update indicator
            $('.step-item').each(function () {

                const stepNumber = parseInt($(this).data('step'));

                $(this).removeClass('active completed');

                if (stepNumber < varGlobal.currentStep) {
                    $(this).addClass('completed');
                } else if (stepNumber === varGlobal.currentStep) {
                    $(this).addClass('active');
                }
            });

            // Update progress
            const percent = (varGlobal.currentStep / varGlobal.totalSteps) * 100;
            $('.progress-line-fill').css('width', percent + '%');
            // localStorage.setItem('apply_step', varGlobal.currentStep);
            if (varGlobal.currentStep === varGlobal.totalSteps) {
                self.renderReviewBeforeSubmit();
            }
        },
        goToStep: function (step) {
            if (step < 1 || step > varGlobal.totalSteps) return;

            varGlobal.currentStep = step;
            self.updateApplyJobUI();
        },
        validateStep: function (step) {
            let isValid = true;
            $('.form-step[data-step="' + step + '"]')
                .find('[required]')
                .each(function () {

                    if ($(this).val().trim() === '') {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });
            return isValid;
        },
        saveDataLocalStorage: function () {
            return;
            const data = $('#applyJobForm').serializeArray();
            const payload = {
                data: data,
                expired_at: Date.now() + (1 * 60 * 1000)
            };

            localStorage.setItem('apply_form', JSON.stringify(payload));
        },
        clearDataLocalStorage: function () {
            if (localStorage.getItem('apply_form')) {
                localStorage.removeItem('apply_form');
            }
            if (localStorage.getItem('apply_step')) {
                localStorage.removeItem('apply_step');
            }
        },
        renderReviewBeforeSubmit: function () {
            let html = '';
            $('#applyJobForm').serializeArray().forEach(function (item) {
                if (!item.name.startsWith('apply_')) return;
                const $field = $('#applyJobForm [name="' + item.name + '"]');
                const label = $field.data('label') || item.name.replace('apply_', '').replaceAll('_', ' ');

                html += `
                    <div class="col-6 mb-2">
                        <div class="form-group">
                            <label>${label}:</label>
                            <p class="form-input">
                                ${item.value}
                            </p>
                        </div>
                    </div>
                `;
            });
            $('#applyJobForm input[type="file"]').each(function () {
                const file = this.files[0];
                const label = $(this).data('label') || '';
                const valDefault = $(this).data('val-default');
                html += `
                    <div class="col-6 mb-2">
                        <div class="form-group">
                            <label>${label}:</label>
                            <p class="form-input">
                                ${file ? file.name : valDefault}
                            </p>
                        </div>
                    </div>
                `;
            });
            $('.review-box').html(html);
        },
        clearData: function () {
            self.clearDataLocalStorage();
            $('#applyJobForm')[0].reset();
            varGlobal.currentStep = 1;
            self.updateApplyJobUI();
        },
        switchStep: function (btnMoveAct) {
            if (btnMoveAct === 'btn-prev') {
                self.goToStep(varGlobal.currentStep - 1);
            } else {
                if (!self.validateStep(varGlobal.currentStep)) return;
                self.goToStep(varGlobal.currentStep + 1);
            }
        },
        submitApplyJob: function () {
            if (!self.validateStep(varGlobal.currentStep)) {
                swal.showErrorMessage('Please complete all required fields before submitting the form.');
                return;
            }
            const isCheckedConfirmData = $('input[name="apply_confirm_information"]').prop('checked');
            if (!isCheckedConfirmData) {
                swal.showErrorMessage('You must accept the Terms & Conditions before submitting.');
                return;
            }
            const url = ajaxUrl + 'apply_the_job';
            const params = "&job_id=" + varGlobal.jobId + "&employer_id=" + varGlobal.employerId + "&candidate_id=" + varGlobal.candidateId
            Ajax.postMultipart(url, 'applyJobForm', params).success(function (res) {
                swal.showSuccessMessage(res.mess);
                self.clearData();
            }).error(function (status, err) {
                swal.showErrorMessage(err);
            });
        }
    }

    var self = apply;

    jQuery(document).ready(function ($) {
        // save data to localstorage
        // $('#applyJobForm').on('input change', 'input, select, textarea', function () {
        //     self.saveDataLocalStorage();
        // });

        // next & prev btn
        $(".btn-move-step").on('click', function () {
            const btnMoveAct = $(this).data('type');
            self.switchStep(btnMoveAct);
        });

        // submit
        $('.btn-submit').on('click', function () {
            self.submitApplyJob();
        });
    });

    return self;
}));
