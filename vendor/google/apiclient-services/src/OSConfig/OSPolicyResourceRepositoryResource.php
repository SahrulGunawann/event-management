<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceRepositoryResource extends \Google\Model
{
  protected $aptType = OSPolicyResourceRepositoryResourceAptRepository::class;
  protected $aptDataType = '';
  protected $gooType = OSPolicyResourceRepositoryResourceGooRepository::class;
  protected $gooDataType = '';
  protected $yumType = OSPolicyResourceRepositoryResourceYumRepository::class;
  protected $yumDataType = '';
  protected $zypperType = OSPolicyResourceRepositoryResourceZypperRepository::class;
  protected $zypperDataType = '';

  
  public function setApt(OSPolicyResourceRepositoryResourceAptRepository $apt)
  {
    $this->apt = $apt;
  }
  
  public function getApt()
  {
    return $this->apt;
  }
  
  public function setGoo(OSPolicyResourceRepositoryResourceGooRepository $goo)
  {
    $this->goo = $goo;
  }
  
  public function getGoo()
  {
    return $this->goo;
  }
  
  public function setYum(OSPolicyResourceRepositoryResourceYumRepository $yum)
  {
    $this->yum = $yum;
  }
  
  public function getYum()
  {
    return $this->yum;
  }
  
  public function setZypper(OSPolicyResourceRepositoryResourceZypperRepository $zypper)
  {
    $this->zypper = $zypper;
  }
  
  public function getZypper()
  {
    return $this->zypper;
  }
}


class_alias(OSPolicyResourceRepositoryResource::class, 'Google_Service_OSConfig_OSPolicyResourceRepositoryResource');
