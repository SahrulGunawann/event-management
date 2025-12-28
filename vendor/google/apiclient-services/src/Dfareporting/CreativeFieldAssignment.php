<?php


namespace Google\Service\Dfareporting;

class CreativeFieldAssignment extends \Google\Model
{
  
  public $creativeFieldId;
  
  public $creativeFieldValueId;

  
  public function setCreativeFieldId($creativeFieldId)
  {
    $this->creativeFieldId = $creativeFieldId;
  }
  
  public function getCreativeFieldId()
  {
    return $this->creativeFieldId;
  }
  
  public function setCreativeFieldValueId($creativeFieldValueId)
  {
    $this->creativeFieldValueId = $creativeFieldValueId;
  }
  
  public function getCreativeFieldValueId()
  {
    return $this->creativeFieldValueId;
  }
}


class_alias(CreativeFieldAssignment::class, 'Google_Service_Dfareporting_CreativeFieldAssignment');
