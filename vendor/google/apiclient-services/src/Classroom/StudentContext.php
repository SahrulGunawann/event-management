<?php


namespace Google\Service\Classroom;

class StudentContext extends \Google\Model
{
  
  public $submissionId;

  
  public function setSubmissionId($submissionId)
  {
    $this->submissionId = $submissionId;
  }
  
  public function getSubmissionId()
  {
    return $this->submissionId;
  }
}


class_alias(StudentContext::class, 'Google_Service_Classroom_StudentContext');
