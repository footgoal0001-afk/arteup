"use strict";
function stableimagefunct() {
    jQuery('#aistableimagesubmitbut').attr('disabled', true);
    var image_placeholder = aiomatic_ajax_object.image_placeholder;
    jQuery("#aiomatic_stable_image_response").attr("src", image_placeholder).fadeIn();
    var instruction = jQuery('#aiomatic_stable_image_instruction').val();
    var image_size = aiomatic_ajax_object.image_size;
    // Show the loading animation
    jQuery('#openai-stable-image-response').html('<div><i class="fas fa-spinner fa-spin"></i></div>');
    if(image_size == 'default' || image_size == '')
    {
        image_size = jQuery( "#model-size-selector option:selected" ).text();
    }
    jQuery.ajax({
        type: 'POST',
        url: aiomatic_ajax_object.ajax_url,
        data: {
            action: 'aiomatic_stable_image_ajax_submit',
            instruction: instruction,
            image_size: image_size,
            nonce: aiomatic_ajax_object.nonce,
        },
        success: function(response) {
            if(response === 'Failed to generate image, please try again later!')
            {
                jQuery('#openai-stable-image-response').html('<div class="text-primary highlight-text-fail" role="status">Failed to generate image, please try again later.</div>');
            }
            else
            {
                if(response == '')
                {
                    jQuery('#openai-stable-image-response').html('<div class="text-primary" role="status">No image was returned. Please try using a different text input.</div>');
                }
                else
                {
                    jQuery("#aiomatic_stable_image_response").attr("src", "data:image/png;base64," + response).fadeIn();
                    jQuery('#openai-stable-image-response').html('');
                }
            }
            jQuery('#aistableimagesubmitbut').attr('disabled', false);
        },
        error: function(error) {
            console.log('Error: ' + error.responseText);
            // Clear the response container
            jQuery('#openai-stable-image-response').html('<div class="text-primary highlight-text-fail" role="status">Failed to image content, try again later.</div>');
            // Enable the submit button
            jQuery('#aistableimagesubmitbut').attr('disabled', false);
        },
    });
}

var recognition;
var recognizing = false;
jQuery(document).ready(function() {

    // Check if the browser supports the Web Speech API
    if ('webkitSpeechRecognition' in window) {
        recognition = new webkitSpeechRecognition();
        recognition.continuous = true;
        recognition.interimResults = true;

        // Start the speech recognition when the button is clicked
        jQuery('#openai-stable-image-speech-button').click(function() {
            if (recognizing) {
                recognition.stop();
                recognizing = false;
            } else {
                recognition.start();
                recognizing = true;
            }
        });

        // Handle the speech recognition results
        recognition.onresult = function(event) {
            for (var i = event.resultIndex; i < event.results.length; ++i) {
                if (event.results[i].isFinal) {
                    jQuery('#aiomatic_stable_image_instruction').val(jQuery('#aiomatic_stable_image_instruction').val() + event.results[i][0].transcript);
                }
            }
            
        };
    }
});