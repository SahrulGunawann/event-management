<?php


namespace Google\Service\Testing;

class DeviceFile extends \Google\Model
{
  protected $obbFileType = ObbFile::class;
  protected $obbFileDataType = '';
  protected $regularFileType = RegularFile::class;
  protected $regularFileDataType = '';

  
  public function setObbFile(ObbFile $obbFile)
  {
    $this->obbFile = $obbFile;
  }
  
  public function getObbFile()
  {
    return $this->obbFile;
  }
  
  public function setRegularFile(RegularFile $regularFile)
  {
    $this->regularFile = $regularFile;
  }
  
  public function getRegularFile()
  {
    return $this->regularFile;
  }
}


class_alias(DeviceFile::class, 'Google_Service_Testing_DeviceFile');
