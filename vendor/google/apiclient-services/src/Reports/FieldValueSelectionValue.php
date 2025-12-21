<?php


namespace Google\Service\Reports;

class FieldValueSelectionValue extends \Google\Model
{
  
  public $badged;
  
  public $displayName;
  
  public $id;

  
  public function setBadged($badged)
  {
    $this->badged = $badged;
  }
  
  public function getBadged()
  {
    return $this->badged;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(FieldValueSelectionValue::class, 'Google_Service_Reports_FieldValueSelectionValue');
