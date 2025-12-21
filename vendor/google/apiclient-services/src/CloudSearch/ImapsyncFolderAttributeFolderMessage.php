<?php


namespace Google\Service\CloudSearch;

class ImapsyncFolderAttributeFolderMessage extends \Google\Model
{
  protected $flagsType = ImapsyncFolderAttributeFolderMessageFlags::class;
  protected $flagsDataType = '';
  
  public $uid;

  
  public function setFlags(ImapsyncFolderAttributeFolderMessageFlags $flags)
  {
    $this->flags = $flags;
  }
  
  public function getFlags()
  {
    return $this->flags;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(ImapsyncFolderAttributeFolderMessage::class, 'Google_Service_CloudSearch_ImapsyncFolderAttributeFolderMessage');
