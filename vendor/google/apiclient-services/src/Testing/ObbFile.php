<?php


namespace Google\Service\Testing;

class ObbFile extends \Google\Model
{
  protected $obbType = FileReference::class;
  protected $obbDataType = '';
  
  public $obbFileName;

  
  public function setObb(FileReference $obb)
  {
    $this->obb = $obb;
  }
  
  public function getObb()
  {
    return $this->obb;
  }
  
  public function setObbFileName($obbFileName)
  {
    $this->obbFileName = $obbFileName;
  }
  
  public function getObbFileName()
  {
    return $this->obbFileName;
  }
}


class_alias(ObbFile::class, 'Google_Service_Testing_ObbFile');
