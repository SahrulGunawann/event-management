<?php


namespace Google\Service\Books;

class DiscoveryclustersClusters extends \Google\Collection
{
  protected $collection_key = 'volumes';
  protected $internal_gapi_mappings = [
        "bannerWithContentContainer" => "banner_with_content_container",
  ];
  protected $bannerWithContentContainerType = DiscoveryclustersClustersBannerWithContentContainer::class;
  protected $bannerWithContentContainerDataType = '';
  
  public $subTitle;
  
  public $title;
  
  public $totalVolumes;
  
  public $uid;
  protected $volumesType = Volume::class;
  protected $volumesDataType = 'array';

  
  public function setBannerWithContentContainer(DiscoveryclustersClustersBannerWithContentContainer $bannerWithContentContainer)
  {
    $this->bannerWithContentContainer = $bannerWithContentContainer;
  }
  
  public function getBannerWithContentContainer()
  {
    return $this->bannerWithContentContainer;
  }
  
  public function setSubTitle($subTitle)
  {
    $this->subTitle = $subTitle;
  }
  
  public function getSubTitle()
  {
    return $this->subTitle;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTotalVolumes($totalVolumes)
  {
    $this->totalVolumes = $totalVolumes;
  }
  
  public function getTotalVolumes()
  {
    return $this->totalVolumes;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
}


class_alias(DiscoveryclustersClusters::class, 'Google_Service_Books_DiscoveryclustersClusters');
