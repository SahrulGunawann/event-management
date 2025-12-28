<?php


namespace Google\Service\CloudSearch;

class ContentReportJustification extends \Google\Model
{
  
  public $userJustification;

  
  public function setUserJustification($userJustification)
  {
    $this->userJustification = $userJustification;
  }
  
  public function getUserJustification()
  {
    return $this->userJustification;
  }
}


class_alias(ContentReportJustification::class, 'Google_Service_CloudSearch_ContentReportJustification');
