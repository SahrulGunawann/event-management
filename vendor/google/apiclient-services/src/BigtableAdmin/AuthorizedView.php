<?php


namespace Google\Service\BigtableAdmin;

class AuthorizedView extends \Google\Model
{
  
  public $deletionProtection;
  
  public $etag;
  
  public $name;
  protected $subsetViewType = GoogleBigtableAdminV2AuthorizedViewSubsetView::class;
  protected $subsetViewDataType = '';

  
  public function setDeletionProtection($deletionProtection)
  {
    $this->deletionProtection = $deletionProtection;
  }
  
  public function getDeletionProtection()
  {
    return $this->deletionProtection;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSubsetView(GoogleBigtableAdminV2AuthorizedViewSubsetView $subsetView)
  {
    $this->subsetView = $subsetView;
  }
  
  public function getSubsetView()
  {
    return $this->subsetView;
  }
}


class_alias(AuthorizedView::class, 'Google_Service_BigtableAdmin_AuthorizedView');
