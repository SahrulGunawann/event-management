<?php


namespace Google\Service\Dfareporting;

class PostalCodesListResponse extends \Google\Collection
{
  protected $collection_key = 'postalCodes';
  
  public $kind;
  protected $postalCodesType = PostalCode::class;
  protected $postalCodesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPostalCodes($postalCodes)
  {
    $this->postalCodes = $postalCodes;
  }
  
  public function getPostalCodes()
  {
    return $this->postalCodes;
  }
}


class_alias(PostalCodesListResponse::class, 'Google_Service_Dfareporting_PostalCodesListResponse');
