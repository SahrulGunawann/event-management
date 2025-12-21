<?php


namespace Google\Service\Testing;

class EnvironmentMatrix extends \Google\Model
{
  protected $androidDeviceListType = AndroidDeviceList::class;
  protected $androidDeviceListDataType = '';
  protected $androidMatrixType = AndroidMatrix::class;
  protected $androidMatrixDataType = '';
  protected $iosDeviceListType = IosDeviceList::class;
  protected $iosDeviceListDataType = '';

  
  public function setAndroidDeviceList(AndroidDeviceList $androidDeviceList)
  {
    $this->androidDeviceList = $androidDeviceList;
  }
  
  public function getAndroidDeviceList()
  {
    return $this->androidDeviceList;
  }
  
  public function setAndroidMatrix(AndroidMatrix $androidMatrix)
  {
    $this->androidMatrix = $androidMatrix;
  }
  
  public function getAndroidMatrix()
  {
    return $this->androidMatrix;
  }
  
  public function setIosDeviceList(IosDeviceList $iosDeviceList)
  {
    $this->iosDeviceList = $iosDeviceList;
  }
  
  public function getIosDeviceList()
  {
    return $this->iosDeviceList;
  }
}


class_alias(EnvironmentMatrix::class, 'Google_Service_Testing_EnvironmentMatrix');
