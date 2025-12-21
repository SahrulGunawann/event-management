<?php


namespace Google\Service\CloudSearch;

class CommunalLabelTag extends \Google\Model
{
  
  public $creatorUserId;
  
  public $labelId;

  
  public function setCreatorUserId($creatorUserId)
  {
    $this->creatorUserId = $creatorUserId;
  }
  
  public function getCreatorUserId()
  {
    return $this->creatorUserId;
  }
  
  public function setLabelId($labelId)
  {
    $this->labelId = $labelId;
  }
  
  public function getLabelId()
  {
    return $this->labelId;
  }
}


class_alias(CommunalLabelTag::class, 'Google_Service_CloudSearch_CommunalLabelTag');
