<?php


namespace Google\Service\NetAppFiles;

class MountOption extends \Google\Model
{
  
  public const PROTOCOL_PROTOCOLS_UNSPECIFIED = 'PROTOCOLS_UNSPECIFIED';
  
  public const PROTOCOL_NFSV3 = 'NFSV3';
  
  public const PROTOCOL_NFSV4 = 'NFSV4';
  
  public const PROTOCOL_SMB = 'SMB';
  
  public const PROTOCOL_ISCSI = 'ISCSI';
  
  public $export;
  
  public $exportFull;
  
  public $instructions;
  
  public $ipAddress;
  
  public $protocol;

  
  public function setExport($export)
  {
    $this->export = $export;
  }
  
  public function getExport()
  {
    return $this->export;
  }
  
  public function setExportFull($exportFull)
  {
    $this->exportFull = $exportFull;
  }
  
  public function getExportFull()
  {
    return $this->exportFull;
  }
  
  public function setInstructions($instructions)
  {
    $this->instructions = $instructions;
  }
  
  public function getInstructions()
  {
    return $this->instructions;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
}


class_alias(MountOption::class, 'Google_Service_NetAppFiles_MountOption');
