import sys
import json
import os

def load_tree(filename):
    script_dir = os.path.dirname(os.path.abspath(__file__))
    file_path = os.path.join(script_dir, filename)
    if not os.path.exists(file_path):
        print(f"Error: Model file not found: {file_path}", file=sys.stderr)
        sys.exit(1)
    with open(file_path, 'r') as f:
        return json.load(f)

def predict(tree, row):
    if isinstance(tree, dict):
        index = tree['index']
        value = tree['value']
        print(f"Predict step: index={index}, value={value}, row_value={row[index]}", file=sys.stderr)
        try:
            if isinstance(value, str):
                branch = tree['left'] if row[index] == value else tree['right']
            else:
                branch = tree['left'] if float(row[index]) < float(value) else tree['right']
            return predict(branch, row)
        except Exception as e:
            print(f"Prediction error: {e}", file=sys.stderr)
            return "Unknown"
    else:
        return tree

if __name__ == '__main__':
    try:
        if len(sys.argv) >= 2:
            input_json = sys.argv[1]
        else:
            input_json = sys.stdin.read()

        input_data = json.loads(input_json)

        tree = load_tree('cart_tree_model.json')
        prediction = predict(tree, input_data)
        print(prediction)

    except Exception as e:
        print(f"Error occurred: {e}", file=sys.stderr)
        sys.exit(1)
