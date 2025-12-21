<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteContentReportJustification extends \Google\Model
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


class_alias(AppsDynamiteContentReportJustification::class, 'Google_Service_CloudSearch_AppsDynamiteContentReportJustification');
