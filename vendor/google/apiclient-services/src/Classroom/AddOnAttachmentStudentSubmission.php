<?php


namespace Google\Service\Classroom;

class AddOnAttachmentStudentSubmission extends \Google\Model
{
  
  public const POST_SUBMISSION_STATE_SUBMISSION_STATE_UNSPECIFIED = 'SUBMISSION_STATE_UNSPECIFIED';
  
  public const POST_SUBMISSION_STATE_NEW = 'NEW';
  
  public const POST_SUBMISSION_STATE_CREATED = 'CREATED';
  
  public const POST_SUBMISSION_STATE_TURNED_IN = 'TURNED_IN';
  
  public const POST_SUBMISSION_STATE_RETURNED = 'RETURNED';
  
  public const POST_SUBMISSION_STATE_RECLAIMED_BY_STUDENT = 'RECLAIMED_BY_STUDENT';
  
  public $pointsEarned;
  
  public $postSubmissionState;

  public function setPointsEarned($pointsEarned)
  {
    $this->pointsEarned = $pointsEarned;
  }
  public function getPointsEarned()
  {
    return $this->pointsEarned;
  }
  
  public function setPostSubmissionState($postSubmissionState)
  {
    $this->postSubmissionState = $postSubmissionState;
  }
  
  public function getPostSubmissionState()
  {
    return $this->postSubmissionState;
  }
}


class_alias(AddOnAttachmentStudentSubmission::class, 'Google_Service_Classroom_AddOnAttachmentStudentSubmission');
