function allowlegalmoves() {
  var board = null;
  var game = new Chess();
  var $status = $("#status");
  var $fen = $("#fen");
  var $pgn = $("#pgn");
  var $moveId = $("#moveId");
  var $moveSource = $("#moveSource");
  var $colorWon = $("#colorWon");
  var moveIdArray = "";
  var moveSourceArray = "";

  var $variantionId = $("#variantionId");
  var $moveIdId = $("#moveIdId");
  var $moveSourceId = $("#moveSourceId");
  var $colorWonId = $("#colorWonId");
  var $savebutton = $("#save");

  function onDragStart(source, piece, position, orientation) {
    // do not pick up pieces if the game is over
    if (game.game_over()) return false;

    // only pick up pieces for the side to move
    if (
      (game.turn() === "w" && piece.search(/^b/) !== -1) ||
      (game.turn() === "b" && piece.search(/^w/) !== -1)
    ) {
      return false;
    }
  }

  function onDrop(source, target, piece) {
    // see if the move is legal
    var move = game.move({
      from: source,
      to: target,
      promotion: "q", // NOTE: always promote to a queen for example simplicity
    });

    // illegal move
    if (move === null) return "snapback";

    updateStatus();

    moveIdArray += piece + source + target + " ";
    moveSourceArray += source + "-" + target + " ";
    $moveId.html(moveIdArray);
    $moveIdId.val(moveIdArray);
    $moveSource.html(moveSourceArray);
    $moveSourceId.val(moveSourceArray);
  }

  // update the board position after the piece snap
  // for castling, en passant, pawn promotion
  function onSnapEnd() {
    board.position(game.fen());
  }

  function updateStatus() {
    var status = "";

    var moveColor = "White";
    if (game.turn() === "b") {
      moveColor = "Black";
      $savebutton.removeClass("dspln");
    }

    var WonColor = "Black";
    if (game.turn() === "b") {
      WonColor = "White";
    }

    // checkmate?
    if (game.in_checkmate()) {
      status = "Game over, " + moveColor + " is in checkmate.";
      $colorWon.html(WonColor);
      $colorWonId.val(WonColor);
      $savebutton.removeClass("dspln");
    }

    // draw?
    else if (game.in_draw()) {
      status = "Game over, drawn position";
    }

    // game still on
    else {
      status = moveColor + " to move";

      // check?
      if (game.in_check()) {
        status += ", " + moveColor + " is in check";
      }
    }

    $status.html(status);
    $fen.html(game.fen());
    $pgn.html(game.pgn());
    $variantionId.val(game.vgn());
  }

  var config = {
    draggable: true,
    position: "start",
    onDragStart: onDragStart,
    onDrop: onDrop,
    onSnapEnd: onSnapEnd,
  };

  board = Chessboard("myBoard", config);

  $("#btnstart").on("click", function () {
    board.start;
    var href = window.location.href;
    window.location.href = href;
  });
  $("#btnflip").on("click", board.flip);

  updateStatus();
}

jQuery("document").ready(function () {
  allowlegalmoves();
});
