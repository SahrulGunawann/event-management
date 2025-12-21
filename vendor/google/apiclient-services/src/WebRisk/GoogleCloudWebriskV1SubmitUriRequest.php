<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1SubmitUriRequest extends \Google\Model
{
  protected $submissionType = GoogleCloudWebriskV1Submission::class;
  protected $submissionDataType = '';

  
  public function setSubmission(GoogleCloudWebriskV1Submission $submission)
  {
    $this->submission = $submission;
  }
  
  public function getSubmission()
  {
    return $this->submission;
  }
}


class_alias(GoogleCloudWebriskV1SubmitUriRequest::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1SubmitUriRequest');
