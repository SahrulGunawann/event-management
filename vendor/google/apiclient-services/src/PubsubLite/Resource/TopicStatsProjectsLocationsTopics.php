<?php


namespace Google\Service\PubsubLite\Resource;

use Google\Service\PubsubLite\ComputeHeadCursorRequest;
use Google\Service\PubsubLite\ComputeHeadCursorResponse;
use Google\Service\PubsubLite\ComputeMessageStatsRequest;
use Google\Service\PubsubLite\ComputeMessageStatsResponse;
use Google\Service\PubsubLite\ComputeTimeCursorRequest;
use Google\Service\PubsubLite\ComputeTimeCursorResponse;


class TopicStatsProjectsLocationsTopics extends \Google\Service\Resource
{
  
  public function computeHeadCursor($topic, ComputeHeadCursorRequest $postBody, $optParams = [])
  {
    $params = ['topic' => $topic, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('computeHeadCursor', [$params], ComputeHeadCursorResponse::class);
  }
  
  public function computeMessageStats($topic, ComputeMessageStatsRequest $postBody, $optParams = [])
  {
    $params = ['topic' => $topic, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('computeMessageStats', [$params], ComputeMessageStatsResponse::class);
  }
  
  public function computeTimeCursor($topic, ComputeTimeCursorRequest $postBody, $optParams = [])
  {
    $params = ['topic' => $topic, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('computeTimeCursor', [$params], ComputeTimeCursorResponse::class);
  }
}


class_alias(TopicStatsProjectsLocationsTopics::class, 'Google_Service_PubsubLite_Resource_TopicStatsProjectsLocationsTopics');
