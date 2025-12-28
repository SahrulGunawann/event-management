<?php


namespace Google\Service\CloudAsset;

class Explanation extends \Google\Model
{
  protected $matchedPermissionsType = Permissions::class;
  protected $matchedPermissionsDataType = 'map';

  
  public function setMatchedPermissions($matchedPermissions)
  {
    $this->matchedPermissions = $matchedPermissions;
  }
  
  public function getMatchedPermissions()
  {
    return $this->matchedPermissions;
  }
}


class_alias(Explanation::class, 'Google_Service_CloudAsset_Explanation');
