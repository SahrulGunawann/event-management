<?php


namespace Google\Service\Compute;

class HttpRouteRuleMatch extends \Google\Collection
{
  protected $collection_key = 'queryParameterMatches';
  
  public $fullPathMatch;
  protected $headerMatchesType = HttpHeaderMatch::class;
  protected $headerMatchesDataType = 'array';
  
  public $ignoreCase;
  protected $metadataFiltersType = MetadataFilter::class;
  protected $metadataFiltersDataType = 'array';
  
  public $pathTemplateMatch;
  
  public $prefixMatch;
  protected $queryParameterMatchesType = HttpQueryParameterMatch::class;
  protected $queryParameterMatchesDataType = 'array';
  
  public $regexMatch;

  
  public function setFullPathMatch($fullPathMatch)
  {
    $this->fullPathMatch = $fullPathMatch;
  }
  
  public function getFullPathMatch()
  {
    return $this->fullPathMatch;
  }
  
  public function setHeaderMatches($headerMatches)
  {
    $this->headerMatches = $headerMatches;
  }
  
  public function getHeaderMatches()
  {
    return $this->headerMatches;
  }
  
  public function setIgnoreCase($ignoreCase)
  {
    $this->ignoreCase = $ignoreCase;
  }
  
  public function getIgnoreCase()
  {
    return $this->ignoreCase;
  }
  
  public function setMetadataFilters($metadataFilters)
  {
    $this->metadataFilters = $metadataFilters;
  }
  
  public function getMetadataFilters()
  {
    return $this->metadataFilters;
  }
  
  public function setPathTemplateMatch($pathTemplateMatch)
  {
    $this->pathTemplateMatch = $pathTemplateMatch;
  }
  
  public function getPathTemplateMatch()
  {
    return $this->pathTemplateMatch;
  }
  
  public function setPrefixMatch($prefixMatch)
  {
    $this->prefixMatch = $prefixMatch;
  }
  
  public function getPrefixMatch()
  {
    return $this->prefixMatch;
  }
  
  public function setQueryParameterMatches($queryParameterMatches)
  {
    $this->queryParameterMatches = $queryParameterMatches;
  }
  
  public function getQueryParameterMatches()
  {
    return $this->queryParameterMatches;
  }
  
  public function setRegexMatch($regexMatch)
  {
    $this->regexMatch = $regexMatch;
  }
  
  public function getRegexMatch()
  {
    return $this->regexMatch;
  }
}


class_alias(HttpRouteRuleMatch::class, 'Google_Service_Compute_HttpRouteRuleMatch');
