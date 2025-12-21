<?php


namespace Google\Service\CloudAsset;

class SoftwarePackage extends \Google\Model
{
  protected $aptPackageType = VersionedPackage::class;
  protected $aptPackageDataType = '';
  protected $cosPackageType = VersionedPackage::class;
  protected $cosPackageDataType = '';
  protected $googetPackageType = VersionedPackage::class;
  protected $googetPackageDataType = '';
  protected $qfePackageType = WindowsQuickFixEngineeringPackage::class;
  protected $qfePackageDataType = '';
  protected $windowsApplicationType = WindowsApplication::class;
  protected $windowsApplicationDataType = '';
  protected $wuaPackageType = WindowsUpdatePackage::class;
  protected $wuaPackageDataType = '';
  protected $yumPackageType = VersionedPackage::class;
  protected $yumPackageDataType = '';
  protected $zypperPackageType = VersionedPackage::class;
  protected $zypperPackageDataType = '';
  protected $zypperPatchType = ZypperPatch::class;
  protected $zypperPatchDataType = '';

  
  public function setAptPackage(VersionedPackage $aptPackage)
  {
    $this->aptPackage = $aptPackage;
  }
  
  public function getAptPackage()
  {
    return $this->aptPackage;
  }
  
  public function setCosPackage(VersionedPackage $cosPackage)
  {
    $this->cosPackage = $cosPackage;
  }
  
  public function getCosPackage()
  {
    return $this->cosPackage;
  }
  
  public function setGoogetPackage(VersionedPackage $googetPackage)
  {
    $this->googetPackage = $googetPackage;
  }
  
  public function getGoogetPackage()
  {
    return $this->googetPackage;
  }
  
  public function setQfePackage(WindowsQuickFixEngineeringPackage $qfePackage)
  {
    $this->qfePackage = $qfePackage;
  }
  
  public function getQfePackage()
  {
    return $this->qfePackage;
  }
  
  public function setWindowsApplication(WindowsApplication $windowsApplication)
  {
    $this->windowsApplication = $windowsApplication;
  }
  
  public function getWindowsApplication()
  {
    return $this->windowsApplication;
  }
  
  public function setWuaPackage(WindowsUpdatePackage $wuaPackage)
  {
    $this->wuaPackage = $wuaPackage;
  }
  
  public function getWuaPackage()
  {
    return $this->wuaPackage;
  }
  
  public function setYumPackage(VersionedPackage $yumPackage)
  {
    $this->yumPackage = $yumPackage;
  }
  
  public function getYumPackage()
  {
    return $this->yumPackage;
  }
  
  public function setZypperPackage(VersionedPackage $zypperPackage)
  {
    $this->zypperPackage = $zypperPackage;
  }
  
  public function getZypperPackage()
  {
    return $this->zypperPackage;
  }
  
  public function setZypperPatch(ZypperPatch $zypperPatch)
  {
    $this->zypperPatch = $zypperPatch;
  }
  
  public function getZypperPatch()
  {
    return $this->zypperPatch;
  }
}


class_alias(SoftwarePackage::class, 'Google_Service_CloudAsset_SoftwarePackage');
