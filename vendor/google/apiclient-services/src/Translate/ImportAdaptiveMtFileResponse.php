<?php


namespace Google\Service\Translate;

class ImportAdaptiveMtFileResponse extends \Google\Model
{
  protected $adaptiveMtFileType = AdaptiveMtFile::class;
  protected $adaptiveMtFileDataType = '';

  
  public function setAdaptiveMtFile(AdaptiveMtFile $adaptiveMtFile)
  {
    $this->adaptiveMtFile = $adaptiveMtFile;
  }
  
  public function getAdaptiveMtFile()
  {
    return $this->adaptiveMtFile;
  }
}


class_alias(ImportAdaptiveMtFileResponse::class, 'Google_Service_Translate_ImportAdaptiveMtFileResponse');
