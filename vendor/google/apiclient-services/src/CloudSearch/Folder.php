<?php


namespace Google\Service\CloudSearch;

class Folder extends \Google\Collection
{
  protected $collection_key = 'message';
  
  public $id;
  protected $messageType = ImapsyncFolderAttributeFolderMessage::class;
  protected $messageDataType = 'array';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(Folder::class, 'Google_Service_CloudSearch_Folder');
