<?php


namespace Google\Service\VMMigrationService;

class ImageImportStep extends \Google\Model
{
  protected $adaptingOsType = AdaptingOSStep::class;
  protected $adaptingOsDataType = '';
  protected $creatingImageType = CreatingImageStep::class;
  protected $creatingImageDataType = '';
  
  public $endTime;
  protected $initializingType = InitializingImageImportStep::class;
  protected $initializingDataType = '';
  protected $loadingSourceFilesType = LoadingImageSourceFilesStep::class;
  protected $loadingSourceFilesDataType = '';
  
  public $startTime;

  
  public function setAdaptingOs(AdaptingOSStep $adaptingOs)
  {
    $this->adaptingOs = $adaptingOs;
  }
  
  public function getAdaptingOs()
  {
    return $this->adaptingOs;
  }
  
  public function setCreatingImage(CreatingImageStep $creatingImage)
  {
    $this->creatingImage = $creatingImage;
  }
  
  public function getCreatingImage()
  {
    return $this->creatingImage;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setInitializing(InitializingImageImportStep $initializing)
  {
    $this->initializing = $initializing;
  }
  
  public function getInitializing()
  {
    return $this->initializing;
  }
  
  public function setLoadingSourceFiles(LoadingImageSourceFilesStep $loadingSourceFiles)
  {
    $this->loadingSourceFiles = $loadingSourceFiles;
  }
  
  public function getLoadingSourceFiles()
  {
    return $this->loadingSourceFiles;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(ImageImportStep::class, 'Google_Service_VMMigrationService_ImageImportStep');
