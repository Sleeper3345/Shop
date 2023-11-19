<?php

namespace App\Search\Elastica;

use Elastica\Exception\InvalidException;
use Elastica\Index;
use Elastica\ResultSet\BuilderInterface;
use Elastica\Search;

/**
 * Class MultiIndex
 * @package App\Search\Elastica
 */
class MultiIndex extends Index
{
    protected array $_indices = [];

    /**
     * @param mixed $index
     * @return self
     */
    public function addIndex(mixed $index): self
    {
        if ($index instanceof Index) {
            $index = $index->getName();
        }

        if (!is_scalar($index)) {
            throw new InvalidException('Invalid param type');
        }

        $this->_indices[] = (string)$index;

        return $this;
    }

    /**
     * @param array $indices
     * @return self
     */
    public function addIndices(array $indices = []): self
    {
        foreach ($indices as $index) {
            $this->addIndex($index);
        }

        return $this;
    }

    /**
     * @return array
     */
    public function getIndices(): array
    {
        return $this->_indices;
    }

    /**
     * @param string $query
     * @param array|int|null $options
     * @param BuilderInterface|null $builder
     * @return Search
     */
    public function createSearch($query = '', $options = null, ?BuilderInterface $builder = null): Search
    {
        $search = new Search($this->getClient(), $builder);

        $search->addIndices($this->getIndices());
        $search->setOptionsAndQuery($options, $query);

        return $search;
    }
}
