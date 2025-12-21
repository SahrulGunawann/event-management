<?php


namespace Google\Service\DoubleClickBidManager;

class PathQueryOptions extends \Google\Collection
{
  protected $collection_key = 'pathFilters';
  protected $channelGroupingType = ChannelGrouping::class;
  protected $channelGroupingDataType = '';
  protected $pathFiltersType = PathFilter::class;
  protected $pathFiltersDataType = 'array';

  
  public function setChannelGrouping(ChannelGrouping $channelGrouping)
  {
    $this->channelGrouping = $channelGrouping;
  }
  
  public function getChannelGrouping()
  {
    return $this->channelGrouping;
  }
  
  public function setPathFilters($pathFilters)
  {
    $this->pathFilters = $pathFilters;
  }
  
  public function getPathFilters()
  {
    return $this->pathFilters;
  }
}


class_alias(PathQueryOptions::class, 'Google_Service_DoubleClickBidManager_PathQueryOptions');
