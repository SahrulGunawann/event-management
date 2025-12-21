<?php


namespace Google\Service\Walletobjects;

class LinksModuleData extends \Google\Collection
{
  protected $collection_key = 'uris';
  protected $urisType = Uri::class;
  protected $urisDataType = 'array';

  
  public function setUris($uris)
  {
    $this->uris = $uris;
  }
  
  public function getUris()
  {
    return $this->uris;
  }
}


class_alias(LinksModuleData::class, 'Google_Service_Walletobjects_LinksModuleData');
