<?php


namespace Google\Service\AndroidPublisher;

class ExpansionFilesUploadResponse extends \Google\Model
{
  protected $expansionFileType = ExpansionFile::class;
  protected $expansionFileDataType = '';

  
  public function setExpansionFile(ExpansionFile $expansionFile)
  {
    $this->expansionFile = $expansionFile;
  }
  
  public function getExpansionFile()
  {
    return $this->expansionFile;
  }
}


class_alias(ExpansionFilesUploadResponse::class, 'Google_Service_AndroidPublisher_ExpansionFilesUploadResponse');
