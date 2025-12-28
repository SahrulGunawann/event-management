<?php


namespace Google\Service\CloudSearch;

class Id extends \Google\Model
{
  
  public $creatorUserId;
  
  public $localId;
  
  public $nameSpace;

  
  public function setCreatorUserId($creatorUserId)
  {
    $this->creatorUserId = $creatorUserId;
  }
  
  public function getCreatorUserId()
  {
    return $this->creatorUserId;
  }
  
  public function setLocalId($localId)
  {
    $this->localId = $localId;
  }
  
  public function getLocalId()
  {
    return $this->localId;
  }
  
  public function setNameSpace($nameSpace)
  {
    $this->nameSpace = $nameSpace;
  }
  
  public function getNameSpace()
  {
    return $this->nameSpace;
  }
}


class_alias(Id::class, 'Google_Service_CloudSearch_Id');
