<?php


namespace Google\Service\DisplayVideo;

class PrismaConfig extends \Google\Model
{
  
  public const PRISMA_TYPE_PRISMA_TYPE_UNSPECIFIED = 'PRISMA_TYPE_UNSPECIFIED';
  
  public const PRISMA_TYPE_PRISMA_TYPE_DISPLAY = 'PRISMA_TYPE_DISPLAY';
  
  public const PRISMA_TYPE_PRISMA_TYPE_SEARCH = 'PRISMA_TYPE_SEARCH';
  
  public const PRISMA_TYPE_PRISMA_TYPE_VIDEO = 'PRISMA_TYPE_VIDEO';
  
  public const PRISMA_TYPE_PRISMA_TYPE_AUDIO = 'PRISMA_TYPE_AUDIO';
  
  public const PRISMA_TYPE_PRISMA_TYPE_SOCIAL = 'PRISMA_TYPE_SOCIAL';
  
  public const PRISMA_TYPE_PRISMA_TYPE_FEE = 'PRISMA_TYPE_FEE';
  protected $prismaCpeCodeType = PrismaCpeCode::class;
  protected $prismaCpeCodeDataType = '';
  
  public $prismaType;
  
  public $supplier;

  
  public function setPrismaCpeCode(PrismaCpeCode $prismaCpeCode)
  {
    $this->prismaCpeCode = $prismaCpeCode;
  }
  
  public function getPrismaCpeCode()
  {
    return $this->prismaCpeCode;
  }
  
  public function setPrismaType($prismaType)
  {
    $this->prismaType = $prismaType;
  }
  
  public function getPrismaType()
  {
    return $this->prismaType;
  }
  
  public function setSupplier($supplier)
  {
    $this->supplier = $supplier;
  }
  
  public function getSupplier()
  {
    return $this->supplier;
  }
}


class_alias(PrismaConfig::class, 'Google_Service_DisplayVideo_PrismaConfig');
