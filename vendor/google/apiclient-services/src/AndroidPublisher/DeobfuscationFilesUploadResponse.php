<?php


namespace Google\Service\AndroidPublisher;

class DeobfuscationFilesUploadResponse extends \Google\Model
{
  protected $deobfuscationFileType = DeobfuscationFile::class;
  protected $deobfuscationFileDataType = '';

  
  public function setDeobfuscationFile(DeobfuscationFile $deobfuscationFile)
  {
    $this->deobfuscationFile = $deobfuscationFile;
  }
  
  public function getDeobfuscationFile()
  {
    return $this->deobfuscationFile;
  }
}


class_alias(DeobfuscationFilesUploadResponse::class, 'Google_Service_AndroidPublisher_DeobfuscationFilesUploadResponse');
