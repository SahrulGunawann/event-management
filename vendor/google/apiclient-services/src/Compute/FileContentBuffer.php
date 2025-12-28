<?php


namespace Google\Service\Compute;

class FileContentBuffer extends \Google\Model
{
  public const FILE_TYPE_BIN = 'BIN';
  public const FILE_TYPE_UNDEFINED = 'UNDEFINED';
  public const FILE_TYPE_X509 = 'X509';
  
  public $content;
  
  public $fileType;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFileType($fileType)
  {
    $this->fileType = $fileType;
  }
  
  public function getFileType()
  {
    return $this->fileType;
  }
}


class_alias(FileContentBuffer::class, 'Google_Service_Compute_FileContentBuffer');
