<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteGroupId extends \Google\Model
{
  protected $dmIdType = AppsDynamiteDmId::class;
  protected $dmIdDataType = '';
  protected $spaceIdType = AppsDynamiteSpaceId::class;
  protected $spaceIdDataType = '';

  
  public function setDmId(AppsDynamiteDmId $dmId)
  {
    $this->dmId = $dmId;
  }
  
  public function getDmId()
  {
    return $this->dmId;
  }
  
  public function setSpaceId(AppsDynamiteSpaceId $spaceId)
  {
    $this->spaceId = $spaceId;
  }
  
  public function getSpaceId()
  {
    return $this->spaceId;
  }
}


class_alias(AppsDynamiteGroupId::class, 'Google_Service_CloudSearch_AppsDynamiteGroupId');
