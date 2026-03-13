<?php

namespace FL\QBJSParserBundle\Model\Filter;

use SplObjectStorage;

class FilterValueCollection
{

    private SplObjectStorage $filterValues;

    public function __construct()
    {
        $this->filterValues = new \SplObjectStorage();
    }

    public function clearAllFilterValues(): FilterValueCollection
    {
        $this->filterValues = new \SplObjectStorage();

        return $this;
    }

    public function addFilterValue(FilterValue $filterValue): FilterValueCollection
    {
        $this->filterValues->attach($filterValue);

        return $this;
    }

    public function removeFilterValue(FilterValue $filterValue): FilterValueCollection
    {
        $this->filterValues->detach($filterValue);

        return $this;
    }

    public function getFilterValues(): SplObjectStorage
    {
        return $this->filterValues;
    }
}
