<?php


namespace Google\Service\Books;

class UsersettingsNotesExport extends \Google\Model
{
  
  public $folderName;
  
  public $isEnabled;

  
  public function setFolderName($folderName)
  {
    $this->folderName = $folderName;
  }
  
  public function getFolderName()
  {
    return $this->folderName;
  }
  
  public function setIsEnabled($isEnabled)
  {
    $this->isEnabled = $isEnabled;
  }
  
  public function getIsEnabled()
  {
    return $this->isEnabled;
  }
}


class_alias(UsersettingsNotesExport::class, 'Google_Service_Books_UsersettingsNotesExport');
