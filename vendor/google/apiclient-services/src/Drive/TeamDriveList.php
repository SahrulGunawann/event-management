<?php


namespace Google\Service\Drive;

class TeamDriveList extends \Google\Collection
{
  protected $collection_key = 'teamDrives';
  
  public $kind;
  
  public $nextPageToken;
  protected $teamDrivesType = TeamDrive::class;
  protected $teamDrivesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTeamDrives($teamDrives)
  {
    $this->teamDrives = $teamDrives;
  }
  
  public function getTeamDrives()
  {
    return $this->teamDrives;
  }
}


class_alias(TeamDriveList::class, 'Google_Service_Drive_TeamDriveList');
