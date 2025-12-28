<?php


namespace Google\Service\MyBusinessBusinessInformation;

class MoreHoursType extends \Google\Model
{
  
  public $displayName;
  
  public $hoursTypeId;
  
  public $localizedDisplayName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHoursTypeId($hoursTypeId)
  {
    $this->hoursTypeId = $hoursTypeId;
  }
  
  public function getHoursTypeId()
  {
    return $this->hoursTypeId;
  }
  
  public function setLocalizedDisplayName($localizedDisplayName)
  {
    $this->localizedDisplayName = $localizedDisplayName;
  }
  
  public function getLocalizedDisplayName()
  {
    return $this->localizedDisplayName;
  }
}


class_alias(MoreHoursType::class, 'Google_Service_MyBusinessBusinessInformation_MoreHoursType');
