<!-- Button to trigger modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#topModal{{ $value->id }}">
  show message
</button>

<!-- Modal -->
<div class="modal fade" id="topModal{{ $value->id }}" tabindex="-1" role="dialog" aria-labelledby="topModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="margin-top: 20px;"> <!-- يظهر فوق -->
    <div class="modal-content" style="border-radius: 12px;">
      <div class="modal-header bg-light border-0">
        <h5 class="modal-title font-weight-bold text-primary" id="topModalLabel">Message From {{ $value->name }}</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-dark">
            {{ $value->message }}
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-dismiss="modal">Close</button>
        {{-- <button type="button" class="btn btn-primary rounded-pill px-4" data-dismiss="modal">OK</button> --}}
      </div>
    </div>
  </div>
</div>
