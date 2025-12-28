<?php


namespace Google\Service\Networkconnectivity;

class ExplicitBuckets extends \Google\Collection
{
  protected $collection_key = 'bounds';
  public $bounds;

  public function setBounds($bounds)
  {
    $this->bounds = $bounds;
  }
  public function getBounds()
  {
    return $this->bounds;
  }
}


class_alias(ExplicitBuckets::class, 'Google_Service_Networkconnectivity_ExplicitBuckets');
