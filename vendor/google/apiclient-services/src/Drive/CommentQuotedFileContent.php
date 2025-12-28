<?php


namespace Google\Service\Drive;

class CommentQuotedFileContent extends \Google\Model
{
  
  public $mimeType;
  
  public $value;

  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(CommentQuotedFileContent::class, 'Google_Service_Drive_CommentQuotedFileContent');
