<?php


namespace Google\Service\Dataform;

class FileOperation extends \Google\Model
{
  protected $deleteFileType = DeleteFile::class;
  protected $deleteFileDataType = '';
  protected $writeFileType = WriteFile::class;
  protected $writeFileDataType = '';

  
  public function setDeleteFile(DeleteFile $deleteFile)
  {
    $this->deleteFile = $deleteFile;
  }
  
  public function getDeleteFile()
  {
    return $this->deleteFile;
  }
  
  public function setWriteFile(WriteFile $writeFile)
  {
    $this->writeFile = $writeFile;
  }
  
  public function getWriteFile()
  {
    return $this->writeFile;
  }
}


class_alias(FileOperation::class, 'Google_Service_Dataform_FileOperation');
