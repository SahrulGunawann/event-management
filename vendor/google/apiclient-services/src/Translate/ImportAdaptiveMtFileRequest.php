<?php


namespace Google\Service\Translate;

class ImportAdaptiveMtFileRequest extends \Google\Model
{
  protected $fileInputSourceType = FileInputSource::class;
  protected $fileInputSourceDataType = '';
  protected $gcsInputSourceType = GcsInputSource::class;
  protected $gcsInputSourceDataType = '';

  
  public function setFileInputSource(FileInputSource $fileInputSource)
  {
    $this->fileInputSource = $fileInputSource;
  }
  
  public function getFileInputSource()
  {
    return $this->fileInputSource;
  }
  
  public function setGcsInputSource(GcsInputSource $gcsInputSource)
  {
    $this->gcsInputSource = $gcsInputSource;
  }
  
  public function getGcsInputSource()
  {
    return $this->gcsInputSource;
  }
}


class_alias(ImportAdaptiveMtFileRequest::class, 'Google_Service_Translate_ImportAdaptiveMtFileRequest');
