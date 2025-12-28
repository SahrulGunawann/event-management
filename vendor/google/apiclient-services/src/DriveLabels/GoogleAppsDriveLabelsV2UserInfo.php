<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2UserInfo extends \Google\Model
{
  
  public $person;

  
  public function setPerson($person)
  {
    $this->person = $person;
  }
  
  public function getPerson()
  {
    return $this->person;
  }
}


class_alias(GoogleAppsDriveLabelsV2UserInfo::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2UserInfo');
