<?php


namespace Google\Service\Dfareporting;

class CreativeGroupAssignment extends \Google\Model
{
  public const CREATIVE_GROUP_NUMBER_CREATIVE_GROUP_ONE = 'CREATIVE_GROUP_ONE';
  public const CREATIVE_GROUP_NUMBER_CREATIVE_GROUP_TWO = 'CREATIVE_GROUP_TWO';
  
  public $creativeGroupId;
  
  public $creativeGroupNumber;

  
  public function setCreativeGroupId($creativeGroupId)
  {
    $this->creativeGroupId = $creativeGroupId;
  }
  
  public function getCreativeGroupId()
  {
    return $this->creativeGroupId;
  }
  
  public function setCreativeGroupNumber($creativeGroupNumber)
  {
    $this->creativeGroupNumber = $creativeGroupNumber;
  }
  
  public function getCreativeGroupNumber()
  {
    return $this->creativeGroupNumber;
  }
}


class_alias(CreativeGroupAssignment::class, 'Google_Service_Dfareporting_CreativeGroupAssignment');
