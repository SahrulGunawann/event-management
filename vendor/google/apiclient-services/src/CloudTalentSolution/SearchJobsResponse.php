<?php


namespace Google\Service\CloudTalentSolution;

class SearchJobsResponse extends \Google\Collection
{
  protected $collection_key = 'matchingJobs';
  
  public $broadenedQueryJobsCount;
  protected $histogramQueryResultsType = HistogramQueryResult::class;
  protected $histogramQueryResultsDataType = 'array';
  protected $locationFiltersType = Location::class;
  protected $locationFiltersDataType = 'array';
  protected $matchingJobsType = MatchingJob::class;
  protected $matchingJobsDataType = 'array';
  protected $metadataType = ResponseMetadata::class;
  protected $metadataDataType = '';
  
  public $nextPageToken;
  protected $spellCorrectionType = SpellingCorrection::class;
  protected $spellCorrectionDataType = '';
  
  public $totalSize;

  
  public function setBroadenedQueryJobsCount($broadenedQueryJobsCount)
  {
    $this->broadenedQueryJobsCount = $broadenedQueryJobsCount;
  }
  
  public function getBroadenedQueryJobsCount()
  {
    return $this->broadenedQueryJobsCount;
  }
  
  public function setHistogramQueryResults($histogramQueryResults)
  {
    $this->histogramQueryResults = $histogramQueryResults;
  }
  
  public function getHistogramQueryResults()
  {
    return $this->histogramQueryResults;
  }
  
  public function setLocationFilters($locationFilters)
  {
    $this->locationFilters = $locationFilters;
  }
  
  public function getLocationFilters()
  {
    return $this->locationFilters;
  }
  
  public function setMatchingJobs($matchingJobs)
  {
    $this->matchingJobs = $matchingJobs;
  }
  
  public function getMatchingJobs()
  {
    return $this->matchingJobs;
  }
  
  public function setMetadata(ResponseMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSpellCorrection(SpellingCorrection $spellCorrection)
  {
    $this->spellCorrection = $spellCorrection;
  }
  
  public function getSpellCorrection()
  {
    return $this->spellCorrection;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(SearchJobsResponse::class, 'Google_Service_CloudTalentSolution_SearchJobsResponse');
