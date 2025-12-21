<?php


namespace Google\Service\AIPlatformNotebooks;

class ResizeDiskRequest extends \Google\Model
{
  protected $bootDiskType = BootDisk::class;
  protected $bootDiskDataType = '';
  protected $dataDiskType = DataDisk::class;
  protected $dataDiskDataType = '';

  
  public function setBootDisk(BootDisk $bootDisk)
  {
    $this->bootDisk = $bootDisk;
  }
  
  public function getBootDisk()
  {
    return $this->bootDisk;
  }
  
  public function setDataDisk(DataDisk $dataDisk)
  {
    $this->dataDisk = $dataDisk;
  }
  
  public function getDataDisk()
  {
    return $this->dataDisk;
  }
}


class_alias(ResizeDiskRequest::class, 'Google_Service_AIPlatformNotebooks_ResizeDiskRequest');
