<?php


namespace Google\Service\Vault;

class TeamDriveInfo extends \Google\Collection
{
  protected $collection_key = 'teamDriveIds';
  
  public $teamDriveIds;

  
  public function setTeamDriveIds($teamDriveIds)
  {
    $this->teamDriveIds = $teamDriveIds;
  }
  
  public function getTeamDriveIds()
  {
    return $this->teamDriveIds;
  }
}


class_alias(TeamDriveInfo::class, 'Google_Service_Vault_TeamDriveInfo');
