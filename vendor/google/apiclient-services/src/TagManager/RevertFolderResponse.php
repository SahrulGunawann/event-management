<?php


namespace Google\Service\TagManager;

class RevertFolderResponse extends \Google\Model
{
  protected $folderType = Folder::class;
  protected $folderDataType = '';

  
  public function setFolder(Folder $folder)
  {
    $this->folder = $folder;
  }
  
  public function getFolder()
  {
    return $this->folder;
  }
}


class_alias(RevertFolderResponse::class, 'Google_Service_TagManager_RevertFolderResponse');
