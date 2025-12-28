<?php


namespace Google\Service\MigrationCenterAPI;

class FstabEntry extends \Google\Model
{
  
  public $file;
  
  public $freq;
  
  public $mntops;
  
  public $passno;
  
  public $spec;
  
  public $vfstype;

  
  public function setFile($file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setFreq($freq)
  {
    $this->freq = $freq;
  }
  
  public function getFreq()
  {
    return $this->freq;
  }
  
  public function setMntops($mntops)
  {
    $this->mntops = $mntops;
  }
  
  public function getMntops()
  {
    return $this->mntops;
  }
  
  public function setPassno($passno)
  {
    $this->passno = $passno;
  }
  
  public function getPassno()
  {
    return $this->passno;
  }
  
  public function setSpec($spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
  
  public function setVfstype($vfstype)
  {
    $this->vfstype = $vfstype;
  }
  
  public function getVfstype()
  {
    return $this->vfstype;
  }
}


class_alias(FstabEntry::class, 'Google_Service_MigrationCenterAPI_FstabEntry');
