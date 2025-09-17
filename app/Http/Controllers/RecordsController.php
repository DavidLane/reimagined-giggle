<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Repositories\RecordRepositoryInterface;
use App\Http\Requests\RecordCreateRequest;
use Illuminate\Http\Request;

class RecordsController extends Controller
{
    public function __construct(private RecordRepositoryInterface $recordRepository)
    {

    }

    public function index(Request $request)
    {
        $query = $request->input('q', '');

        if ($query) {
            $records = $this->recordRepository->search($query);
        } else {
            $records = $this->recordRepository->all();
        }

        return view('records.index')->with([
            'records' => $records
        ]);
    }

    public function show($recordId)
    {
        $record = $this->recordRepository->find($recordId);

        return view('records.show')->with([
            'record' => $record,
            'index' => $recordId
        ]);
    }

    public function create()
    {
        return view('records.create');
    }

    public function store(RecordCreateRequest $request)
    {
        $this->recordRepository->create($request->all());
        $request->session()->flash('success', 'Record created');

        return redirect(route('records.index'));
    }

    public function edit(int $recordId)
    {
        $record = $this->recordRepository->find($recordId);
        return view('records.edit')->with([
            'record' => $record,
            'index' => $recordId
        ]);
    }

    public function update(int $recordId, RecordCreateRequest $request)
    {
        $data = $request->all();
        $this->recordRepository->update($recordId, $data);

        $request->session()->flash('success', 'Record updated');

        return redirect(route('records.index'));
    }

    public function destroy(int $recordId, Request $request)
    {
        $this->recordRepository->delete($recordId);

        $request->session()->flash('success', 'Record deleted');

        return redirect(route('records.index'));
    }
}
