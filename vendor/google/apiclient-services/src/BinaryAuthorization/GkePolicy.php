<?php


namespace Google\Service\BinaryAuthorization;

class GkePolicy extends \Google\Collection
{
  protected $collection_key = 'checkSets';
  protected $checkSetsType = CheckSet::class;
  protected $checkSetsDataType = 'array';
  protected $imageAllowlistType = ImageAllowlist::class;
  protected $imageAllowlistDataType = '';

  
  public function setCheckSets($checkSets)
  {
    $this->checkSets = $checkSets;
  }
  
  public function getCheckSets()
  {
    return $this->checkSets;
  }
  
  public function setImageAllowlist(ImageAllowlist $imageAllowlist)
  {
    $this->imageAllowlist = $imageAllowlist;
  }
  
  public function getImageAllowlist()
  {
    return $this->imageAllowlist;
  }
}


class_alias(GkePolicy::class, 'Google_Service_BinaryAuthorization_GkePolicy');
