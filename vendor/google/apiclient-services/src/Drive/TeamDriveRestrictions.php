<?php


namespace Google\Service\Drive;

class TeamDriveRestrictions extends \Google\Model
{
  
  public $adminManagedRestrictions;
  
  public $copyRequiresWriterPermission;
  
  public $domainUsersOnly;
  protected $downloadRestrictionType = DownloadRestriction::class;
  protected $downloadRestrictionDataType = '';
  
  public $sharingFoldersRequiresOrganizerPermission;
  
  public $teamMembersOnly;

  
  public function setAdminManagedRestrictions($adminManagedRestrictions)
  {
    $this->adminManagedRestrictions = $adminManagedRestrictions;
  }
  
  public function getAdminManagedRestrictions()
  {
    return $this->adminManagedRestrictions;
  }
  
  public function setCopyRequiresWriterPermission($copyRequiresWriterPermission)
  {
    $this->copyRequiresWriterPermission = $copyRequiresWriterPermission;
  }
  
  public function getCopyRequiresWriterPermission()
  {
    return $this->copyRequiresWriterPermission;
  }
  
  public function setDomainUsersOnly($domainUsersOnly)
  {
    $this->domainUsersOnly = $domainUsersOnly;
  }
  
  public function getDomainUsersOnly()
  {
    return $this->domainUsersOnly;
  }
  
  public function setDownloadRestriction(DownloadRestriction $downloadRestriction)
  {
    $this->downloadRestriction = $downloadRestriction;
  }
  
  public function getDownloadRestriction()
  {
    return $this->downloadRestriction;
  }
  
  public function setSharingFoldersRequiresOrganizerPermission($sharingFoldersRequiresOrganizerPermission)
  {
    $this->sharingFoldersRequiresOrganizerPermission = $sharingFoldersRequiresOrganizerPermission;
  }
  
  public function getSharingFoldersRequiresOrganizerPermission()
  {
    return $this->sharingFoldersRequiresOrganizerPermission;
  }
  
  public function setTeamMembersOnly($teamMembersOnly)
  {
    $this->teamMembersOnly = $teamMembersOnly;
  }
  
  public function getTeamMembersOnly()
  {
    return $this->teamMembersOnly;
  }
}


class_alias(TeamDriveRestrictions::class, 'Google_Service_Drive_TeamDriveRestrictions');
