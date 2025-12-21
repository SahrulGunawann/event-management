<?php


namespace Google\Service\CloudSearch;

class GroupId extends \Google\Model
{
  protected $dmIdType = DmId::class;
  protected $dmIdDataType = '';
  protected $spaceIdType = SpaceId::class;
  protected $spaceIdDataType = '';

  
  public function setDmId(DmId $dmId)
  {
    $this->dmId = $dmId;
  }
  
  public function getDmId()
  {
    return $this->dmId;
  }
  
  public function setSpaceId(SpaceId $spaceId)
  {
    $this->spaceId = $spaceId;
  }
  
  public function getSpaceId()
  {
    return $this->spaceId;
  }
}


class_alias(GroupId::class, 'Google_Service_CloudSearch_GroupId');
