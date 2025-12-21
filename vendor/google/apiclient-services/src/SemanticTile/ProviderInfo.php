<?php


namespace Google\Service\SemanticTile;

class ProviderInfo extends \Google\Model
{
  public $description;

  public function setDescription($description)
  {
    $this->description = $description;
  }
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(ProviderInfo::class, 'Google_Service_SemanticTile_ProviderInfo');
