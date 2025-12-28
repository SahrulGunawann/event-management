<?php


namespace Google\Service\Drive;

class About extends \Google\Collection
{
  protected $collection_key = 'teamDriveThemes';
  
  public $appInstalled;
  
  public $canCreateDrives;
  
  public $canCreateTeamDrives;
  protected $driveThemesType = AboutDriveThemes::class;
  protected $driveThemesDataType = 'array';
  
  public $exportFormats;
  
  public $folderColorPalette;
  
  public $importFormats;
  
  public $kind;
  
  public $maxImportSizes;
  
  public $maxUploadSize;
  protected $storageQuotaType = AboutStorageQuota::class;
  protected $storageQuotaDataType = '';
  protected $teamDriveThemesType = AboutTeamDriveThemes::class;
  protected $teamDriveThemesDataType = 'array';
  protected $userType = User::class;
  protected $userDataType = '';

  
  public function setAppInstalled($appInstalled)
  {
    $this->appInstalled = $appInstalled;
  }
  
  public function getAppInstalled()
  {
    return $this->appInstalled;
  }
  
  public function setCanCreateDrives($canCreateDrives)
  {
    $this->canCreateDrives = $canCreateDrives;
  }
  
  public function getCanCreateDrives()
  {
    return $this->canCreateDrives;
  }
  
  public function setCanCreateTeamDrives($canCreateTeamDrives)
  {
    $this->canCreateTeamDrives = $canCreateTeamDrives;
  }
  
  public function getCanCreateTeamDrives()
  {
    return $this->canCreateTeamDrives;
  }
  
  public function setDriveThemes($driveThemes)
  {
    $this->driveThemes = $driveThemes;
  }
  
  public function getDriveThemes()
  {
    return $this->driveThemes;
  }
  
  public function setExportFormats($exportFormats)
  {
    $this->exportFormats = $exportFormats;
  }
  
  public function getExportFormats()
  {
    return $this->exportFormats;
  }
  
  public function setFolderColorPalette($folderColorPalette)
  {
    $this->folderColorPalette = $folderColorPalette;
  }
  
  public function getFolderColorPalette()
  {
    return $this->folderColorPalette;
  }
  
  public function setImportFormats($importFormats)
  {
    $this->importFormats = $importFormats;
  }
  
  public function getImportFormats()
  {
    return $this->importFormats;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMaxImportSizes($maxImportSizes)
  {
    $this->maxImportSizes = $maxImportSizes;
  }
  
  public function getMaxImportSizes()
  {
    return $this->maxImportSizes;
  }
  
  public function setMaxUploadSize($maxUploadSize)
  {
    $this->maxUploadSize = $maxUploadSize;
  }
  
  public function getMaxUploadSize()
  {
    return $this->maxUploadSize;
  }
  
  public function setStorageQuota(AboutStorageQuota $storageQuota)
  {
    $this->storageQuota = $storageQuota;
  }
  
  public function getStorageQuota()
  {
    return $this->storageQuota;
  }
  
  public function setTeamDriveThemes($teamDriveThemes)
  {
    $this->teamDriveThemes = $teamDriveThemes;
  }
  
  public function getTeamDriveThemes()
  {
    return $this->teamDriveThemes;
  }
  
  public function setUser(User $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(About::class, 'Google_Service_Drive_About');
