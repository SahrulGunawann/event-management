<?php


namespace Google\Service\HangoutsChat;

class CustomEmojiPayload extends \Google\Model
{
  
  public $fileContent;
  
  public $filename;

  
  public function setFileContent($fileContent)
  {
    $this->fileContent = $fileContent;
  }
  
  public function getFileContent()
  {
    return $this->fileContent;
  }
  
  public function setFilename($filename)
  {
    $this->filename = $filename;
  }
  
  public function getFilename()
  {
    return $this->filename;
  }
}


class_alias(CustomEmojiPayload::class, 'Google_Service_HangoutsChat_CustomEmojiPayload');
