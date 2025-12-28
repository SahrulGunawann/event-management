<?php


namespace Google\Service\CloudSearch;

class UpdateSubject extends \Google\Model
{
  
  public $subject;

  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
}


class_alias(UpdateSubject::class, 'Google_Service_CloudSearch_UpdateSubject');
