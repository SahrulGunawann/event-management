<?php


namespace Google\Service\OSConfig;

class InventorySoftwarePackage extends \Google\Model
{
  protected $aptPackageType = InventoryVersionedPackage::class;
  protected $aptPackageDataType = '';
  protected $cosPackageType = InventoryVersionedPackage::class;
  protected $cosPackageDataType = '';
  protected $googetPackageType = InventoryVersionedPackage::class;
  protected $googetPackageDataType = '';
  protected $qfePackageType = InventoryWindowsQuickFixEngineeringPackage::class;
  protected $qfePackageDataType = '';
  protected $windowsApplicationType = InventoryWindowsApplication::class;
  protected $windowsApplicationDataType = '';
  protected $wuaPackageType = InventoryWindowsUpdatePackage::class;
  protected $wuaPackageDataType = '';
  protected $yumPackageType = InventoryVersionedPackage::class;
  protected $yumPackageDataType = '';
  protected $zypperPackageType = InventoryVersionedPackage::class;
  protected $zypperPackageDataType = '';
  protected $zypperPatchType = InventoryZypperPatch::class;
  protected $zypperPatchDataType = '';

  
  public function setAptPackage(InventoryVersionedPackage $aptPackage)
  {
    $this->aptPackage = $aptPackage;
  }
  
  public function getAptPackage()
  {
    return $this->aptPackage;
  }
  
  public function setCosPackage(InventoryVersionedPackage $cosPackage)
  {
    $this->cosPackage = $cosPackage;
  }
  
  public function getCosPackage()
  {
    return $this->cosPackage;
  }
  
  public function setGoogetPackage(InventoryVersionedPackage $googetPackage)
  {
    $this->googetPackage = $googetPackage;
  }
  
  public function getGoogetPackage()
  {
    return $this->googetPackage;
  }
  
  public function setQfePackage(InventoryWindowsQuickFixEngineeringPackage $qfePackage)
  {
    $this->qfePackage = $qfePackage;
  }
  
  public function getQfePackage()
  {
    return $this->qfePackage;
  }
  
  public function setWindowsApplication(InventoryWindowsApplication $windowsApplication)
  {
    $this->windowsApplication = $windowsApplication;
  }
  
  public function getWindowsApplication()
  {
    return $this->windowsApplication;
  }
  
  public function setWuaPackage(InventoryWindowsUpdatePackage $wuaPackage)
  {
    $this->wuaPackage = $wuaPackage;
  }
  
  public function getWuaPackage()
  {
    return $this->wuaPackage;
  }
  
  public function setYumPackage(InventoryVersionedPackage $yumPackage)
  {
    $this->yumPackage = $yumPackage;
  }
  
  public function getYumPackage()
  {
    return $this->yumPackage;
  }
  
  public function setZypperPackage(InventoryVersionedPackage $zypperPackage)
  {
    $this->zypperPackage = $zypperPackage;
  }
  
  public function getZypperPackage()
  {
    return $this->zypperPackage;
  }
  
  public function setZypperPatch(InventoryZypperPatch $zypperPatch)
  {
    $this->zypperPatch = $zypperPatch;
  }
  
  public function getZypperPatch()
  {
    return $this->zypperPatch;
  }
}


class_alias(InventorySoftwarePackage::class, 'Google_Service_OSConfig_InventorySoftwarePackage');
